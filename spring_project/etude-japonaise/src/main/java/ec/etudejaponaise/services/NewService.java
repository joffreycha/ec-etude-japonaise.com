package ec.etudejaponaise.services;

import org.springframework.data.domain.Page;

import ec.etudejaponaise.models.News;

public interface NewService {

	public News save(News n);
	
	public Page<News> findPartial(int page);
	public News findById(Long id);
	
	public News update(News n);
	
	public void deleteById(Long id);

}

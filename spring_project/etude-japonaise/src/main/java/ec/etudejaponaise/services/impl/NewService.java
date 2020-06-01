package ec.etudejaponaise.services.impl;

import java.util.List;

import ec.etudejaponaise.models.News;

public interface NewService {

	public News save(News n);
	
	public List<News> findAll();
	public News findById(Long id);
	
	public News update(News n);
	
	public void deleteById(Long id);

}

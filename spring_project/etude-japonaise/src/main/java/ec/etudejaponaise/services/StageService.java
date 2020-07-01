package ec.etudejaponaise.services;

import org.springframework.data.domain.Page;

import ec.etudejaponaise.models.Stage;

public interface StageService {

	public Stage save(Stage s);
	
	public Page<Stage> findPartial(int page);
	public Stage findById(Long id);
	
	public Stage update(Stage s);
	
	public void deleteById(Long id);

}
